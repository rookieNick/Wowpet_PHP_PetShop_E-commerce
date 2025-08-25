<?php 
session_start();
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');


$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

// Assign category data to variables with fallback defaults
$description = $newPromo['description'] ?? '';
$discount = $newPromo['discount'] ?? '';
$startDate = $newPromo['startDate'] ?? '';
$endDate = $newPromo['endDate'] ?? '';
$errorMessages = $_SESSION['errors'] ?? [];
$success = isset($_GET['success']) ? $_GET['success'] : null;

// Clear errors after displaying
unset($_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>WOWPET | Add Promotion</title>
        <link rel="icon" type="image/png" href="../../assets/images/logo3.png"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Boxicons CSS -->
        <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
        <link href="../../assets/css/staffStyle.css" rel="stylesheet">
        <link href="../../assets/css/addItem.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <?php include (__DIR__ . '/../../templates/manageNavBar.php');?>

        <form action="/controllers/addPromoController.php" method="post" id="addItemForm">
            <div class="paddingLR90" id="addItemContainer">
                <div class="flexWrap">
                    <div class="padding20px" id="addItemCardBody">
                        <div class="flexWrap">
                            <div class="paddingLR15">
                                <h3 class="smallBlueHeader">Add New Promotion</h3>
                            </div>
                            <div class="paddingLR15 marginBottom1">
                                <label for="description">Description</label>
                                <?php html_text('description', "class='inputForm width100 inputHighlight' id='description' required"); ?>
                            </div>
                            <div class="paddingLR15 maxwidth25">
                                <label for="discount">Discount Percentage</label>
                                <?php html_number('discount', 1, 99, 1, "class='inputForm width100 inputHighlight' id='discount' required"); ?>
                            </div>
                            <div class="paddingLR15 maxwidth375">
                                <label for="validdate">Start Date</label>
                                    <?php html_date('startDate', "class='inputForm width100 inputHighlight' id='startDate' required"); ?>
                                </div>
                            <div class="paddingLR15 maxwidth375">
                                <label for="validdate">End Date</label>
                                    <?php html_date('endDate', "class='inputForm width100 inputHighlight' id='endDate' required"); ?>
                                </div>
                            <!-- Hidden fields for pop out msg checking -->
                            <?php html_hidden('startDateStr', "value='$startDate' id='startDateStr'"); ?>
                            <?php html_hidden('endDateStr', "value='$endDate' id='endDateStr'"); ?>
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
                                <?php html_submit('addBtn', 'Add', "class='blueBtn inputForm margintop10' id='addBtn'"); ?>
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
