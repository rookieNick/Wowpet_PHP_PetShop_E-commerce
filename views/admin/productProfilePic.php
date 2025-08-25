<?php
session_start();
require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/database/categoryDA.php');
require_once(__DIR__ . '/../../includes/database/productImgDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsAdmin($user);

$categoryDA = new CategoryDA();
$productDA = new productDA();
$productImgDA = new ProductImgDA();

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
    <title>Product Photo</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <link rel="stylesheet" href="../../assets/css/productProfilePic.css" />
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




                    <div class="form-section">
                        <div class="left-form-section">
                            ID
                            <div class="field input-field">
                                <input type="text" placeholder="ID" class="input form-control" name="id" id="id" disabled required value="<?= htmlspecialchars($id) ?>">
                                <input type="hidden" name="productID" id="productID" value="<?= $id ?>">
                            </div>


                            <div class="right-form-section">

                            </div>
                        </div>

                        <br> <br>

                        Photo Upload
                        <div class="field input-field">
                            <form action="/controllers/productProfilePicController.php" method="post" enctype="multipart/form-data">
                                <input type="file" name="photos[]" id="photos" multiple accept="image/*" required>
                                <input type="hidden" name="productID" value="<?= $id ?>">

                                <input type="submit" name="addProductPic" id='addProductPic' value="Add" class="btn btn-primary">
                            </form>


                        </div>

                        <p>Existing Photos</p>
                        <div class="photo-gallery">
                            <?php foreach ($images as $image) { ?>
                                <div class="photo-container">
                                    <form action="/controllers/productProfilePicController.php" method="post">
                                        <input type="hidden" name="productImageID" value="<?= $image['productImageId'] ?>">
                                        <input type="hidden" name="productID" value="<?= $id ?>">
                                        <button type="submit" name="deleteProductPic" class="delete-button">x</button>
                                        <img src="<?= $image['imagePath'] ?>" class="file-preview">
                                    </form>
                                </div>
                            <?php } ?>
                        </div>
                    </div>






                </div>
            </div>
        </section>

    </div>
    <script src="../../assets/js/adminDarkMode.js"></script>
</body>

</html>