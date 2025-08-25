<?php
session_start();

require_once(__DIR__ . '/../../includes/utilities/generateCategoryId.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);
$newCategory = $_SESSION['newCategory'] ?? [];

// Generate new category ID
$id = generateCategoryId();

// Assign category data to variables with fallback defaults
$pet_types = $newCategory['pet_type'] ?? '';
$supplies_type = $newCategory['supplies_type'] ?? '';
$errorMessages = $_SESSION['errors'] ?? [];
// Clear errors after displaying
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Add Category</title>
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
                    <header>Add Category</header>
                    <form action="/controllers/addCategoryController.php" method="post" enctype="multipart/form-data">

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
                                <h6 style="color:green">Success! Category has been added successfully.</h6>
                            </div>
                        <?php endif; ?>

                        <div class="form-section">
                            <div class="left-form-section">
                                ID
                                <div class="field input-field">
                                    <input type="text" placeholder="ID" class="input inputForm" name="id" id="id" disabled required value="<?= htmlspecialchars($id) ?>">
                                </div>
                                Pet Type
                                <div class="field input-field">
                                    <input type="text" placeholder="Cat, Dog, etc" class="input inputForm inputHighlight" name="pet_type" id="pet_type" required value="<?= htmlspecialchars($pet_types) ?>">
                                </div>
                            </div>
                            <div class="right-form-section">
                                Supplies Type
                                <div class="field input-field">
                                    <input type="text" placeholder="Food, Bed, etc" class="input inputForm inputHighlight" name="supplies_type" id="supplies_type" required value="<?= htmlspecialchars($supplies_type) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="field button-field" id="categoryAddBtn">
                            <input type="submit" id="createBtn" name="createBtn" class="btn blueBtn" value="CREATE" />
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </div>


    <script src="../../assets/js/adminDarkMode.js"></script>
</body>

</html>
