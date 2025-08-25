<?php
require_once(__DIR__ . '/../includes/database/productDA.php');
require_once(__DIR__ . '/../includes/database/productImgDA.php');
require_once(__DIR__ . '/../includes/database/categoryDA.php');
require_once(__DIR__ . '/../includes/utilities/generateProductId.php');
require_once(__DIR__ . '/../includes/utilities/generateProductImgId.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $user = $_SESSION['user'];

    // Initialize variables
    $errors = [];
    $productDA = new ProductDA();
    $productImgDA = new ProductImgDA();
    $categoryDA = new CategoryDA();

    $productID = $_POST['productID'];


    if (isset($_POST['addProductPic'])) {


        // Handle file upload
        $photoPaths = [];
        $uploadDirectory = __DIR__ . '/../assets/uploads/';

        //$totalFiles = count($_FILES['photos']['name']);
        $baseProductImgId = generateProductImgId(); // Call generateProductImgId only once
        $imgIndex = (int)substr($baseProductImgId, -4); // Extract the numeric part of the base ID

        if (!empty($_FILES['photos']['name'][0])) {
            foreach ($_FILES['photos']['tmp_name'] as $index => $tmpName) {
                if ($_FILES['photos']['error'][$index] === UPLOAD_ERR_OK) {
                    $originalName = basename($_FILES['photos']['name'][$index]);
                    // Extract the extension using pathinfo
                    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                    $dateTime = date('Ymd_His'); // Format: YYYYMMDD_HHMMSS
                    $uniqueFileName = 'product_' . $productID . '_' . $dateTime . '_' . str_pad($imgIndex, 4, '0', STR_PAD_LEFT) . '.' . $extension;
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
                            'productId' => $productID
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

            header("Location: /views/admin/productProfilePic.php?id=" . $productID . "&success=1");
            exit;
        }

        // If there are errors, redirect back with error messages
        $_SESSION['errors'] = $errors;
        header("Location: /views/admin/productProfilePic.php?id=" . $productID . "&error=1");
        exit;
    } else if (isset($_POST['deleteProductPic'])) {
        $productImageID = $_POST['productImageID'] ?? '';

        // Fetch the image path from the database before deletion
        $imageDetails = $productImgDA->getImagesByProductImgId($productImageID); // Assumes you have this method in productImgDA
        $imagePath = $imageDetails['imagePath'] ?? '';


        if ($productImgDA->deleteImageById($productImageID)) {

            // Check if the file exists before attempting to delete
            $absolutePath = __DIR__ . '/..' . $imagePath; // Convert relative path to absolute
            if (file_exists($absolutePath)) {
                unlink($absolutePath); // Delete the file from the folder
            }




            header("Location: /views/admin/productProfilePic.php?id=" . $_POST['productID'] . "&success=1");
            exit;
        } else {
            $errors[] = "Failed to delete photo";
            header("Location: /views/admin/productProfilePic.php?id=" . $_POST['productID'] . "&error=1");
            exit;
        }
    }
}
