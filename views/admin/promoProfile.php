<?php 
session_start(); 
require_once(__DIR__ . '/../../includes/database/promotionDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

$promoDA = new PromotionDA();
$promoId = isset($_GET['id']) ? $_GET['id'] : -1;

$promotion = $promoDA->getPromotionById($promoId);
// Check promotion status
$status = ($promotion && $promotion['STATUS']) ? "Active" : "Inactive";

// Get success parameter from the request
$success = isset($_GET['success']) ? $_GET['success'] : null;

$newPromo = isset($_SESSION['newPromo']) ? $_SESSION['newPromo'] : null;

if($newPromo){
    // Assign category data to variables with fallback defaults
    $description = $newPromo['description'] ?? '';
    $discount = $newPromo['discount'] ?? '';
    $startDate = $newPromo['startDate'] ?? '';
    $endDate = $newPromo['endDate'] ?? '';
}
else{
    // Assign category data to ori data
    $description = $promotion['DESCRIPTION'] ?? '';
    $discount = $promotion['DISCOUNT'] ?? '';
    $startDate = $promotion['STARTDATE'] ?? '';
    $endDate = $promotion['ENDDATE'] ?? '';
}

$errorMessages = $_SESSION['errors'] ?? [];
// Clear errors after displaying
unset($_SESSION['errors']);
unset($_SESSION['newPromo']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>WOWPET | Promotion Details</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <link href="../../assets/css/staffStyle.css" rel="stylesheet">
    <link href="../../assets/css/addItem.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
    <?php include (__DIR__ . '/../../templates/manageNavBar.php');?>

    <form action="/controllers/promoProfileController.php" method="post" id="itemProfileForm">
        <div class="paddingLR90" id="itemProfileContainer">
            <div class="flexWrap">
                <div class="padding20px" id="itemProfileCardBody">
                    <div class="flexWrap">
                        <div class="paddingLR15 marginBottom1">
                            <h3 class="smallBlueHeader">Edit Promotion</h3>
                        </div>
                        <div class="paddingLR15 marginBottom1">
                            <label for="id">Promotion ID</label>
                            <input type="text" class="inputForm width100 inputHighlight readOnly" id="promoId" name="promoId" value="<?= $promoId ?>" readonly>
                        </div>
                        <div class="paddingLR15 marginBottom1">
                            <label for="description">Description</label>
                            <input type="text" class="inputForm width100 inputHighlight" id="description" name="description" required value="<?= $description ?>">
                        </div>
                        <div class="paddingLR15 maxwidth25 marginBottom1">
                            <label for="discount">Discount Percentage</label>
                            <input type="number" step="1" min="1" max="99" class="inputForm width100 inputHighlight" id="discount" name="discount" required value="<?= $discount ?>">
                        </div>
                        <div class="paddingLR15 maxwidth375 marginBottom1">
                            <label for="startDate">Start Date</label>
                            <input type="date" class="inputForm width100 inputHighlight" id="startDate" name="startDate" required value="<?= $startDate ?>">
                        </div>
                        <div class="paddingLR15 maxwidth375 marginBottom1">
                            <label for="endDate">End Date</label>
                            <input type="date" class="inputForm width100 inputHighlight" id="endDate" name="endDate" required value="<?= $endDate ?>">
                        </div>
                        <!-- Hidden fields for pop out msg checking -->
                        <input type="hidden" id="startDateStr" value="<?= $startDate ?>">
                        <input type="hidden" id="endDateStr" value="<?= $endDate ?>">
                    </div>
                    <?php if ($success !== null && $success === "1"): ?>
                    <div class="form-link">
                        <span class="successGreen">Voucher updated successfully!</span>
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
                                <?php if ($promotion && $promotion['STATUS']): ?>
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
    <script src="../../assets/js/statusFilter.js"></script>
</body>
</html>
