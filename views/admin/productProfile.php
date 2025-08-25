<?php
session_start();
require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/database/categoryDA.php');
require_once(__DIR__ . '/../../includes/database/productImgDA.php');
require_once(__DIR__ . '/../../includes/database/productYtDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsAdmin($user);

$categoryDA = new CategoryDA();
$productDA = new productDA();
$productImgDA = new ProductImgDA();
$productYtDA = new productYtDA();

$suppliesTypes = $categoryDA->getDistinctSuppliesTypes();
$petTypes = $categoryDA->getDistinctPetTypes();

$productId = $_GET['id'];
$product = $productDA->getProductById($productId);
$images = $productImgDA->getImagesByProductId($productId);

// Assign product data to variables with fallback defaults
$id = $product['productID'] ?? '';
$name = $product['NAME'] ?? '';
$description = $product['DESCRIPTION'] ?? '';
$price = $product['UNITPRICE'] ?? '';
$categoryID = $product['CATEGORYID'] ?? '';
$stock = $product['STOCKQTY'] ?? '';
$status = $product['ISACTIVE'] ?? '';
$created_by = $product['CREATEDBY'] ?? '';
$updated_by = $product['UPDATEDBY'] ?? '';
$created_date = $product['CREATEDDATE'] ?? '';
$updated_date = $product['UPDATEDDATE'] ?? '';

$productYt = $productYtDA->getProductYtLinksByProductId($id);
$yt_link = $productYt[0]['prod_yt_link'] ?? '';


$category = $categoryDA->getSuppliesAndPetTypeByCategoryId($categoryID);
$petType = $category['pet_type'] ?? '';
$suppliesType = $category['supplies_type'] ?? '';


$errorMessages = $_SESSION['errors'] ?? [];
// Clear errors after displaying
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Product Profile</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <link rel="stylesheet" href="../../assets/css/productProfile.css" />
    <!-- Logo CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/blockInspect.js"></script>
    </head>

<body>
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>

    <div class="body-content">

        <!-- Add Product -->

        <section class="content" id="addProduct">
            <div class="form signup" id="addProductForm">
                <div class="form-content">
                    <header>Product Profile</header>

                    <form action="/controllers/productProfileController.php" method="post">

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
                                <h6 style="color:green">Success! Product has been updated successfully.</h6>
                            </div>
                        <?php endif; ?>

                        <!-- Display success message -->
                        <?php if (isset($_GET['deactivate']) && $_GET['deactivate'] == 1) : ?>
                            <div>
                                <h6 style="color:green">Success! Product has been deactivated.</h6>
                            </div>
                        <?php endif; ?>

                        <!-- Display success message -->
                        <?php if (isset($_GET['activate']) && $_GET['activate'] == 1) : ?>
                            <div>
                                <h6 style="color:green">Success! Product has been activated.</h6>
                            </div>
                        <?php endif; ?>




                        <div class="form-section">
                            <div class="left-form-section">
                                ID
                                <div class="field input-field">
                                    <input type="text" placeholder="ID" class="input form-control" name="id" id="id" disabled required value="<?= htmlspecialchars($id) ?>">
                                    <input type="hidden" name="productID" id="productID" value="<?= $id ?>">
                                </div>
                                Product Name
                                <div class="field input-field">
                                    <input type="text" placeholder="Product Name" class="input form-control" name="productName" id="productName" required value="<?= htmlspecialchars($name) ?>">
                                </div>
                                Description
                                <div class="field input-field">
                                    <input type="text" placeholder="Description" class="input form-control" name="description" id="description" required value="<?= htmlspecialchars($description) ?>">
                                </div>
                                Price
                                <div class="field input-field">
                                    <input type="number" step="0.01" placeholder="Price" class="input form-control" name="price" id="price" required value="<?= htmlspecialchars($price) ?>">
                                </div>
                                
                            </div>

                            <div class="right-form-section">
                                Pet Type
                                <div class="field input-field">
                                    <select name="petType" id="petType" class="form-control" required>
                                        <option value="" disabled selected>Select Pet Type</option>
                                        <?php foreach ($petTypes as $petTypeOption) : ?>
                                            <option value="<?= htmlspecialchars($petTypeOption) ?>" <?= $petType === $petTypeOption ? 'selected' : '' ?>><?= htmlspecialchars($petTypeOption) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                Supplies Type
                                <div class="field input-field">
                                    <select name="suppliesType" id="suppliesType" class="form-control" required>
                                        <option value="" disabled selected>Select Supplies Type</option>
                                        <?php foreach ($suppliesTypes as $suppliesTypeOption) : ?>
                                            <option value="<?= htmlspecialchars($suppliesTypeOption) ?>" <?= $suppliesType === $suppliesTypeOption ? 'selected' : '' ?>><?= htmlspecialchars($suppliesTypeOption) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                Stock
                                <div class="field input-field">
                                    <input type="number" placeholder="Stock" class="input form-control" name="stock" id="stock" required value="<?= htmlspecialchars($stock) ?>">
                                </div>
                                Youtube Video Integration Link
                                <div class="field input-field">
                                    <input type="text" placeholder="Youtube Link" class="input form-control" name="yt_link" id="yt_link" value="<?= htmlspecialchars($yt_link) ?>">
                                </div>

                            </div>
                        </div>

                        <a href="productProfilePic.php?id=<?= $id ?>">Manage Product Photos</a>


                        <div id="fileList" class="file-list">
                            <?php foreach ($images as $image) { ?>
                                <img src="<?= $image['imagePath'] ?>" class="file-preview">
                            <?php } ?>
                        </div>



                        <div class="field button-field" id="productBtn">
                            <div class="updateBtnContainer">
                                <input type="submit" id="updateBtn" name="updateBtn" class="btn btn-primary" value="UPDATE" />
                            </div>
                            <div class="statusBtnContainer">
                                <?php if ($status == "Active") { ?>
                                    <input type="submit" id="deactivateBtn" name="deactivateBtn" class="btn btn-danger" value="DEACTIVATE" />
                                <?php } else { ?>
                                    <input type="submit" id="activateBtn" name="activateBtn" class="btn btn-success" value="ACTIVATE" />
                                <?php } ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </div>

    <script src="../../assets/js/adminDarkMode.js"></script>
</body>

</html>