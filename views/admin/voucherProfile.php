<?php 
session_start(); 
require_once(__DIR__ . '/../../includes/database/vouchersDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

$voucherDA = new voucherDA();

$voucherId = isset($_GET['id']) ? $_GET['id'] : -1;
$thisVoucher = $voucherDA->getVoucherById($voucherId);


// Get success parameter from the request
$success = isset($_GET['success']) ? $_GET['success'] : null;

$newVoucher = $_SESSION['newVoucher'] ?? '';
if($newVoucher){
    // Assign category data to variables with fallback defaults
    $description = $newVoucher['description'] ?? '';
    $discountPercent = $newVoucher['discountPercent'] ?? '';
    $limitedPrice = $newVoucher['limitedPrice'] ?? '';
    $pointsRequired = $newVoucher['pointsRequired'] ?? '';
}
else{
    $description = $thisVoucher['description'] ?? '';
    $discountPercent = $thisVoucher['discountPercent'] ?? '';
    $limitedPrice = $thisVoucher['limitedPrice'] ?? '';
    $pointsRequired = $thisVoucher['points_required'] ?? '';
}
$errorMessages = $_SESSION['errors'] ?? [];

// Clear after displaying
unset($_SESSION['errors']);
unset($_SESSION['newVoucher']);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>WOWPET | Voucher Details</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <link href="../../assets/css/staffStyle.css" rel="stylesheet">
    <link href="../../assets/css/addItem.css" rel="stylesheet">
</head>
<body>
    <?php include (__DIR__ . '/../../templates/manageNavBar.php');?>
    <form action="/controllers/voucherProfileController.php" method="post" id="itemProfileForm">
        <div class="paddingLR90" id="itemProfileContainer">
            <div class="flexWrap">
                <div class="padding20px" id="itemProfileCardBody">
                    <div class="flexWrap">
                        <div class="paddingLR15 marginBottom1">
                            <h3 class="smallBlueHeader">Edit Voucher</h3>
                        </div>
                        <div class="paddingLR15 marginBottom1">
                            <label for="id">Voucher ID</label>
                            <input type="text" class="inputForm width100 inputHighlight readOnly" id="voucherId" name="voucherId" value="<?= htmlspecialchars($voucherId) ?>" readonly>
                        </div>
                        <div class="paddingLR15 marginBottom1">
                            <label for="description">Description</label>
                            <input type="text" class="inputForm width100 inputHighlight" id="description" name="description" value="<?= htmlspecialchars($description) ?>" required>
                        </div>
                        <div class="paddingLR15 maxwidth33 marginBottom1">
                            <label for="discount">Discount Percentage</label>
                            <input type="number" step="1" min="1" max="99" class="inputForm width100 inputHighlight" id="discountPercent" name="discountPercent" value="<?= htmlspecialchars($discountPercent) ?>" required>
                        </div>
                        <div class="paddingLR15 maxwidth33 marginBottom1">
                            <label for="limitedPrice">Limited Price (RM)</label>
                            <input type="number" step="0.01" min="0" class="inputForm width100 inputHighlight" id="limitedPrice" name="limitedPrice" value="<?= htmlspecialchars($limitedPrice) ?>" required>
                        </div>
                        <div class="paddingLR15 maxwidth33 marginBottom1">
                            <label for="pointsRequired">Points Required</label>
                            <input type="number" step="1" min="0" class="inputForm width100 inputHighlight" id="pointsRequired" name="pointsRequired" value="<?= htmlspecialchars($pointsRequired) ?>" required>
                        </div>
                    </div>
                    <?php if ($success !== null && $success === "1"): ?>
                    <div class="form-link">
                        <span style="color:greenyellow">Voucher updated successfully!</span>
                    </div>
                    <?php elseif (!empty($errorMessages)): ?>
                        <div class="form-link">
                            <?php foreach ($errorMessages as $error): ?>
                                <span class="error-messages"><?= htmlspecialchars($error) ?></span><br>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="flexWrap">
                        <div class="paddingLR15">
                            <div class="flexEnd">
                                <input type="submit" id="updateBtn" name="updateBtn" class="blueBtn inputForm marginleft4" value="Update"/>
                                <?php if ($thisVoucher && $thisVoucher['status']): ?>
                                    <input type="submit" id="deactivateBtn" name="deactivateBtn" class="redBtn inputForm marginleft4" value="Deactivate"/>
                                <?php else: ?>
                                    <input type="submit" id="activateBtn" name="activateBtn" class="greenBtn inputForm marginleft4" value="Activate"/>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <script src="../../assets/js/adminDarkMode.js"></script>
</body>
</html>
