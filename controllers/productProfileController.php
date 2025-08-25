<?php
require_once(__DIR__ . '/../includes/database/productDA.php');
require_once(__DIR__ . '/../includes/database/productImgDA.php');
require_once(__DIR__ . '/../includes/database/categoryDA.php');
require_once(__DIR__ . '/../includes/utilities/generateProductId.php');
require_once(__DIR__ . '/../includes/utilities/generateProductImgId.php');
require_once(__DIR__ . '/../includes/utilities/generateProductYtId.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = $_SESSION['user'];

    // Initialize variables
    $errors = [];
    $productDA = new ProductDA();
    $productImgDA = new ProductImgDA();
    $categoryDA = new CategoryDA();
    $productYtDA = new productYtDA();


    // Fetch form data
    $id = trim($_POST['productID'] ?? '');
    $productName = trim($_POST['productName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $petType = trim($_POST['petType'] ?? ''); // Changed to petType
    $suppliesType = trim($_POST['suppliesType'] ?? ''); // Changed to suppliesType
    $stock = trim($_POST['stock'] ?? '');
    $updatedBy = $user['id'] ?? '';
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $updatedDate = date("Y-m-d H:i:s");

    $tempProduct = $productDA->getProductById($id);
    $isActive = $tempProduct['ISACTIVE'];
    
    $yt_link = $_POST['yt_link'] ?? '';

    if (isset($_POST['updateBtn'])) {

        // Validate inputs
        if (empty($productName) || strlen($productName) > 255) {
            $errors[] = "Product Name is required and must not exceed 255 characters.";
        }
        if (empty($description)) {
            $errors[] = "Description is required.";
        }
        if (!is_numeric($price) || $price <= 0) {
            $errors[] = "Price must be a positive number.";
        }
        if (!ctype_digit($stock) || $stock < 0) {
            $errors[] = "Stock must be a non-negative integer.";
        }
        // Get category ID based on petType and suppliesType
        $categoryId = $categoryDA->getCategoryIdBySuppliesAndPetType($suppliesType, $petType);
        if (!$categoryId) {
            $errors[] = "Invalid category. Please check the pet type and supplies type.";
        }


        // If validation passes, create the new product
        if (empty($errors)) {
            $updatedProduct = [
                'productID' => $id,
                'NAME' => $productName,
                'DESCRIPTION' => $description,
                'UNITPRICE' => $price,
                'CATEGORYID' => $categoryId, // Use the fetched category ID
                'STOCKQTY' => $stock,
                'ISACTIVE' => $isActive,
                'UPDATEDBY' => $updatedBy,
                'UPDATEDDATE' => $updatedDate
            ];

            if ($productDA->updateProduct($updatedProduct)) {

                $productYt = [
                    'product_yt_id' => generateProductYtId(),
                    'product_id' => $id,
                    'prod_yt_link' => $yt_link
                ];

                // Check if the product already has a YouTube link
                $existingProductYtLinks = $productYtDA->getProductYtLinksByProductId($id);

                if (count($existingProductYtLinks) > 0) {
                    // If record exists, update it
                    $productYt['product_yt_id'] = $existingProductYtLinks[0]['product_yt_id']; // Keep the existing ID
                    $productYtDA->updateProductYtLink($productYt);
                } else {
                    // If no record exists, insert a new one
                    $productYtDA->addProductYtLink($productYt);
                }



                unset($_SESSION['updatedProduct']);

                var_dump($productYt);
                header("Location: /views/admin/productProfile.php?id=" . $id . "&success=1");
                exit;
            } else {
                $errors[] = "Failed to add product. Please try again.";
            }
        }

        // If there are errors, redirect back with error messages
        $_SESSION['updatedProduct'] = [
            'productName' => $productName,
            'description' => $description,
            'price' => $price,
            'categoryID' => $categoryId, // Use the fetched category ID
            'stock' => $stock,
            'prod_yt_link' => $yt_link
        ];

        $_SESSION['errors'] = $errors;
        header("Location: /views/admin/productProfile.php?id=" . $id . "&error=1");
        exit;
    } else if (isset($_POST['deactivateBtn'])) {
        $deletedBy = $_SESSION['user']['id'];
        $deletedDate = date("Y-m-d H:i:s");

        if ($productDA->deactivateProduct($id, $deletedBy, $deletedDate)) {
            header("Location: /views/admin/productProfile.php?id=" . $id . "&deactivate=1");
            exit;
        } else {
            $errors[] = "Failed to delete user. Please try again.";
        }
    } else if (isset($_POST['activateBtn'])) {
        $activatedBy = $_SESSION['user']['id'];
        $activatedDate = date("Y-m-d H:i:s");

        if ($productDA->activateProduct($id, $activatedBy, $activatedDate)) {
            header("Location: /views/admin/productProfile.php?id=" . $id . "&activate=1");
            exit;
        } else {
            $errors[] = "Failed to delete user. Please try again.";
        }
    }
}
