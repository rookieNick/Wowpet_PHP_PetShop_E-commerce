<?php 
session_start();
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

// Assign category data to variables with fallback defaults
$newVoucher = $_SESSION['newVoucher'] ?? '';

$description = $newVoucher['description'] ?? '';
$discount = $newVoucher['discount'] ?? '';
$limitedPrice = $newVoucher['limitedPrice'] ?? '';
$pointsRequired = $newVoucher['pointsRequired'] ?? '';
$success = isset($_GET['success']) ? $_GET['success'] : null;


$errorMessages = $_SESSION['errors'] ?? [];

// Clear after displaying
unset($_SESSION['errors']);
unset($_SESSION['newVoucher']);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>WOWPET | Add Voucher</title>
        <link rel="icon" type="image/png" href="../../assets/images/logo3.png"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Boxicons CSS -->
        <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
        <link href="../../assets/css/staffStyle.css" rel="stylesheet">
        <link href="../../assets/css/addItem.css" rel="stylesheet">
    </head>
    <body>
        <?php include (__DIR__ . '/../../templates/manageNavBar.php');?>

        <form action="/controllers/addVoucherController.php" method="post" id="addItemForm">
            <div class="paddingLR90" id="addItemContainer">
                <div class="flexWrap">
                    <div class="padding20px" id="addItemCardBody">
                        <div class="flexWrap">
                            <div class="paddingLR15">
                                <h3 class="smallBlueHeader">Add New Voucher</h3>
                            </div>
                            <div class="paddingLR15 marginBottom1">
                                <label for="description">Description</label>
                                <?php html_text('description', "class='inputForm width100 inputHighlight' id='description' required"); ?>
                            </div>
                            <div class="paddingLR15 maxwidth33 marginBottom1">
                                <label for="discount">Discount Percentage</label>
                                <?php html_number('discount', 1, 99, 1, "class='inputForm width100 inputHighlight' id='discount' required"); ?>
                            </div>
                            <div class="paddingLR15 maxwidth33 marginBottom1">
                                <label for="limitedPrice">Limited Price (RM)</label>
                                    <?php html_number('limitedPrice', 0, '', 0.01, "class='inputForm width100 inputHighlight' id='limitedPrice' required"); ?>
                                </div>
                            <div class="paddingLR15 maxwidth33 marginBottom1">
                                <label for="pointsRequired">Points Required</label>
                                    <?php html_number('pointsRequired', 0, '', 1, "class='inputForm width100 inputHighlight' id='pointsRequired' required"); ?>
                                </div>
                        </div>
                        <?php if ($success !== null && $success === "1"): ?>
                            <div class="form-link">
                                <span class="successGreen">Voucher Added successfully!</span>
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
                                    <?php html_submit('addBtn', 'Add Voucher', "class='blueBtn inputForm margintop10'"); ?>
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
