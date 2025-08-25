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
    $id = generateProductId();
    $productName = trim($_POST['productName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $petType = trim($_POST['petType'] ?? ''); // Changed to petType
    $suppliesType = trim($_POST['suppliesType'] ?? ''); // Changed to suppliesType
    $type = trim($_POST['type'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $createdBy = $user['id'] ?? '';
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $createdDate = date("Y-m-d H:i:s");
    $isActive = "Active";
    $yt_link = $_POST['yt_link'] ?? '';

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

    // Handle file upload
    $photoPaths = [];
    $uploadDirectory = __DIR__ . '/../assets/uploads/';

    $totalFiles = count($_FILES['photos']['name']);
    $baseProductImgId = generateProductImgId(); // Call generateProductImgId only once
    $imgIndex = (int)substr($baseProductImgId, -4); // Extract the numeric part of the base ID

    if (!empty($_FILES['photos']['name'][0])) {
        foreach ($_FILES['photos']['tmp_name'] as $index => $tmpName) {
            if ($_FILES['photos']['error'][$index] === UPLOAD_ERR_OK) {
                $originalName = basename($_FILES['photos']['name'][$index]);
                // Extract the extension using pathinfo
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                $dateTime = date('Ymd_His'); // Format: YYYYMMDD_HHMMSS
                $uniqueFileName = 'product_' . $id . '_' . $dateTime . '_' . str_pad($imgIndex, 4, '0', STR_PAD_LEFT) . '.' . $extension;
                $filePath = $uploadDirectory . $uniqueFileName;

                if (move_uploaded_file($tmpName, $filePath)) {
                    $relativePath = str_replace(__DIR__ . '/../', '/', $filePath);
                    $photoPaths[] = $relativePath;

                    // Save image record to productImgDA

                    // Generate a unique productImageId for each image
                    $productImageId = substr($baseProductImgId, 0, -4) . str_pad($imgIndex, 4, '0', STR_PAD_LEFT);

                    $imageRecord = [
                        'productImageId' => $productImageId,
                        'imagePath' => $relativePath,
                        'productId' => $id
                    ];
                    $productImgDA->addImage($imageRecord);

                    $imgIndex++; // Increment index for each image

                } else {
                    $errors[] = "Failed to upload file: $originalName.";
                }
            } else {
                $errors[] = "Error uploading file: $originalName.";
            }
        }
    }

    // If validation passes, create the new product
    if (empty($errors)) {
        $newProduct = [
            'productId' => $id,
            'productName' => $productName,
            'description' => $description,
            'price' => $price,
            'categoryID' => $categoryId, // Use the fetched category ID
            'type' => $type,
            'stock' => $stock,
            'isActive' => $isActive,
            'created_by' => $createdBy,
            'created_date' => $createdDate
        ];

        if ($productDA->addProduct($newProduct)) {

            $productYt = [
                'product_yt_id' => generateProductYtId(),
                'product_id' => $id,
                'prod_yt_link' => $yt_link
            ];
            $productYtDA->addProductYtLink($productYt);

            unset($_SESSION['newItem']);

            header("Location: /views/admin/addProduct.php?success=1");
            exit;
        } else {
            $errors[] = "Failed to add product. Please try again.";
        }
    }

    // If there are errors, redirect back with error messages
    $_SESSION['newItem'] = [
        'productName' => $productName,
        'description' => $description,
        'price' => $price,
        'petType' => $petType, // Save petType
        'suppliesType' => $suppliesType, // Save suppliesType
        'type' => $type,
        'stock' => $stock,
        'prod_yt_link' => $yt_link
    ];

    $_SESSION['errors'] = $errors;
    header("Location: /views/admin/addProduct.php?error=1");
    exit;
}
