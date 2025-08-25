<?php
require_once(__DIR__ . '/../includes/database/reviewDA.php');
require_once(__DIR__ . '/../includes/database/reviewImgDA.php');
require_once(__DIR__ . '/../includes/utilities/generateReviewImgId.php');
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = $_SESSION['user'];

    $reviewDA = new ReviewDA();
    $reviewImgDA = new ReviewImgDA();

    if (isset($_POST['reviewSubmitBtn'])) {


        // Fetch form data
        $reviewId = $_POST['reviewId'] ?? ''; // Assume the review ID is sent from the form
        $productId = $_POST['productId'] ?? '';
        $ratingStar = $_POST['rating'] ?? '';
        $content = trim($_POST['review_content'] ?? '');
        $updatedDate = date("Y-m-d H:i:s");

        // Update the existing review
        $updatedReview = [
            'REVIEWID' => $reviewId,
            'RATING_STAR' => $ratingStar,
            'CONTENT' => $content,
            'UPDATEDDATE' => $updatedDate
        ];

        $reviewDA->updateReview($updatedReview);

        // Handle review image uploads (if any)
        $uploadDirectory = __DIR__ . '/../assets/uploads/';
        $reviewImages = $_FILES['review_img'] ?? [];

        $baseReviewImgId = generateReviewImgId(); // Generate the base ID for images
        $imgIndex = (int)substr($baseReviewImgId, -4); // Extract the numeric part of the base ID

        if (!empty($reviewImages['name'][0])) {
            foreach ($reviewImages['tmp_name'] as $index => $tmpName) {
                if ($reviewImages['error'][$index] === UPLOAD_ERR_OK) {
                    $originalName = basename($reviewImages['name'][$index]);
                    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                    $dateTime = date('Ymd_His');
                    $uniqueFileName = 'review_' . $reviewId . '_' . $dateTime . '_' . str_pad($imgIndex, 4, '0', STR_PAD_LEFT) . '.' . $extension;
                    $filePath = $uploadDirectory . $uniqueFileName;

                    if (move_uploaded_file($tmpName, $filePath)) {
                        $relativePath = str_replace(__DIR__ . '/../', '/', $filePath);

                        // Generate a unique image ID for each new image
                        $reviewImageId = substr($baseReviewImgId, 0, -4) . str_pad($imgIndex, 4, '0', STR_PAD_LEFT);

                        $imageRecord = [
                            'review_img_id' => $reviewImageId,
                            'review_img_path' => $relativePath,
                            'review_id' => $reviewId
                        ];

                        $reviewImgDA->addReviewImage($imageRecord);
                        $imgIndex++;
                    }
                }
            }
        }

        // Redirect to a success page
        header("Location: /views/product/productDetail.php?id=$productId&success=1");
        exit;
    }

    if (isset($_POST['reviewDeleteBtn'])) {
        $reviewId = $_POST['reviewId'] ?? null;
        $productId = $_POST['productId'] ?? '';


        try {
            // Get all images associated with the review
            $images = $reviewImgDA->getImagesByReviewId($reviewId);

            // Delete each image file from the server
            foreach ($images as $image) {
                $imagePath = __DIR__ . '/..' . $image['review_img_path'];
                if (file_exists($imagePath)) {
                    unlink($imagePath); // Delete the file
                }
            }

            // Delete all associated review images from the database
            $reviewImgDA->deleteImagesByReviewId($reviewId);

            // Delete the review
            $reviewDA->deleteReviewById($reviewId);

            // Redirect to a success page
            header("Location: /views/product/productDetail.php?id=$productId&delete_success=1");
            exit;
        } catch (Exception $e) {
            error_log("Error deleting review: " . $e->getMessage());
            header("Location: /views/product/productDetail.php?id=$productId&delete_error=1");
            exit;
        }
    }
}
