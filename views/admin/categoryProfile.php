<?php
session_start();

require_once(__DIR__ . '/../../includes/utilities/generateCategoryId.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
require_once(__DIR__ . '/../../includes/database/categoryDA.php');


$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

$categoryDA = new CategoryDA();

// Fetch category data for the given ID
$categoryId = $_GET['id'] ?? '';
$category = $categoryDA->getCategoryByCategoryId($categoryId);


$errorMessages = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Category Profile</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <link rel="stylesheet" href="../../assets/css/addCategory.css" />
    <!-- Logo CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/blockInspect.js"></script>
    </head>

<body>
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>

    <div class="body-content">

        <!-- Add Category -->
        <section class="content" id="addCategory">
            <div class="form signup" id="addCategoryForm">
                <div class="form-content">
                    <header>Category Profile</header>
                    <form action="/controllers/categoryProfileController.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="categoryID" value="<?= $category['categoryID'] ?>">

                        <!-- Display error messages -->
                        <?php if (!empty($errorMessages)) : ?>
                            <div>
                                <h6 style="color:red">Error! Please follow the format below:</h6>
                                <?php foreach ($errorMessages as $index => $message) : ?>
                                    <div style="color:red"><?php echo ($index + 1) . ". " . htmlspecialchars($message); ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Display success message -->
                        <?php if (isset($_GET['success']) && $_GET['success'] == 1) : ?>
                            <div>
                                <h6 style="color:green">Success! Category has been updated successfully.</h6>
                            </div>
                        <?php endif; ?>

                        <div class="form-section">
                            <div class="left-form-section">
                                ID
                                <div class="field input-field">
                                    <input type="text" placeholder="ID" class="input inputForm" name="id" id="id" disabled required value="<?= $category['categoryID'] ?>">
                                </div>
                                Pet Type
                                <div class="field input-field">
                                    <input type="text" placeholder="Cat, Dog, etc" class="input inputForm inputHighlight" name="pet_type" id="pet_type" required value="<?= $category['pet_type'] ?>">
                                </div>
                            </div>
                            <div class="right-form-section">
                                Supplies Type
                                <div class="field input-field">
                                    <input type="text" placeholder="Food, Bed, etc" class="input inputForm inputHighlight" name="supplies_type" id="supplies_type" required value="<?= $category['supplies_type'] ?>">
                                </div>
                            </div>
                        </div>

                        <div class="field button-field" id="categoryUpdateBtn">
                            <input type="submit" id="updateBtn" name="updateBtn" class="btn blueBtn" value="UPDATE" />
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </div>


    <script src="../../assets/js/adminDarkMode.js"></script>
</body>

</html>
