<?php
session_start();

require_once(__DIR__ . '/../../includes/utilities/generateProductId.php');
require_once(__DIR__ . '/../../includes/database/categoryDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsAdmin($user);

$categoryDA = new CategoryDA();
// Fetch distinct values for filters
$suppliesTypes = $categoryDA->getDistinctSuppliesTypes();
$petTypes = $categoryDA->getDistinctPetTypes();

$newProduct = $_SESSION['newProduct'] ?? [];

// Generate new product ID
$id = generateProductId();

// Assign product data to variables with fallback defaults
$productName = $newProduct['productName'] ?? '';
$description = $newProduct['description'] ?? '';
$price = $newProduct['price'] ?? '';
$type = $newProduct['type'] ?? '';
$stock = $newProduct['stock'] ?? '';
$yt_link = $newProduct['prod_yt_link'] ?? '';

$petType = $newProduct['petType'] ?? '';
$suppliesType = $newProduct['suppliesType'] ?? '';

$errorMessages = $_SESSION['errors'] ?? [];
// Clear errors after displaying
unset($_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Add Product</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <link rel="stylesheet" href="../../assets/css/addProduct.css" />
    <!-- Boxicons CSS -->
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
                    <header>Add Product</header>
                    <?php if (isset($_GET['errorImport'])) : ?>
                        <div>
                            <h6 style="color:red"><?= $_GET['errorImport'] ?></h6>
                        </div>
                    <?php endif; ?>
                    <form class="csv_form" action="/controllers/batchCreateProductController.php" method="POST" enctype="multipart/form-data">
                        <label for="csv_file">Upload CSV File:</label> <br>
                        <input type="file" name="csv_file" id="csv_file" accept=".csv, .txt" required>
                        <button type="submit">Import</button>
                    </form>

                    <form action="/controllers/addProductController.php" method="post" enctype="multipart/form-data">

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
                                <h6 style="color:green">Success! Product has been added successfully.</h6>
                            </div>
                        <?php endif; ?>



                        <div class="form-section">
                            <div class="left-form-section">
                                ID
                                <div class="field input-field">
                                    <input type="text" placeholder="ID" class="input form-control" name="id" id="id" disabled required value="<?= htmlspecialchars($id) ?>">
                                </div>
                                Product Name
                                <div class="field input-field">
                                    <input type="text" placeholder="Product Name" class="input form-control" name="productName" id="productName" required value="<?= htmlspecialchars($productName) ?>">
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

                        Photo Upload
                        <div class="field input-field">
                            <input type="file" name="photos[]" id="photos" multiple accept="image/*">

                            <div id="uploadArea" class="upload-area">
                                Drag & Drop photos here
                            </div>

                            <div id="fileList" class="file-list"></div>
                        </div>


                        <div class="field button-field" id="productAddBtn">
                            <input type="submit" id="createBtn" name="createBtn" class="btn btn-primary" value="CREATE" />
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </div>

    <!-- Back to manage products -->
    <section class="content" id="manageProduct">
        <div class="manageHead">
            <a href="manageProduct.php" class="nav-link">
                <span class="link">Back</span>
            </a>
        </div>
    </section>

    <script src="../../assets/js/uploadDragDrop.js"></script>
    <script src="../../assets/js/adminDarkMode.js"></script>
</body>

</html>