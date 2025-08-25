<?php 
require_once(__DIR__ . '/../includes/database/reviewDA.php');
require_once(__DIR__ . '/../includes/database/reviewImgDA.php');
require_once(__DIR__ . '/../includes/utilities/generateReviewId.php');
require_once(__DIR__ . '/../includes/utilities/generateReviewImgId.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = $_SESSION['user'];

    $reviewDA = new ReviewDA();
    $reviewImgDA = new ReviewImgDA();

    // Fetch form data
    $reviewId = generateReviewId();
    $ratingStar = $_POST['rating'] ?? '';
    $content = trim($_POST['review_content'] ?? '');
    $productId = $_POST['productId'] ?? '';
    $createdBy = $user['id'] ?? '';
    $createdDate = date("Y-m-d H:i:s");
    $isActive = "True";

    // Create the new review
    $newReview = [
        'REVIEWID' => $reviewId,
        'RATING_STAR' => $ratingStar,
        'CONTENT' => $content,
        'ACCOUNTID' => $createdBy,
        'PRODUCTID' => $productId,
        'ISACTIVE' => $isActive,
        'CREATEDDATE' => $createdDate
    ];

    $reviewDA->addReview($newReview);

    // Handle review image uploads (if any)
    $uploadDirectory = __DIR__ . '/../assets/uploads/';
    $reviewImages = $_FILES['review_img'] ?? [];

    
    $uploadedPaths = [];


    $baseReviewImgId = generateReviewImgId(); // Call generateProductImgId only once
    $imgIndex = (int)substr($baseReviewImgId, -4); // Extract the numeric part of the base ID

    if (!empty($reviewImages['name'][0])) {
        foreach ($reviewImages['tmp_name'] as $index => $tmpName) {
            if ($reviewImages['error'][$index] === UPLOAD_ERR_OK) {
                $originalName = basename($reviewImages['name'][$index]);
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                date_default_timezone_set('Asia/Kuala_Lumpur');
                $dateTime = date('Ymd_His');
                $uniqueFileName = 'review_' . $reviewId . '_' . $dateTime . '_' . str_pad($imgIndex, 4, '0', STR_PAD_LEFT) . '.' . $extension;
                $filePath = $uploadDirectory . $uniqueFileName;

                if (move_uploaded_file($tmpName, $filePath)) {
                    $relativePath = str_replace(__DIR__ . '/../', '/', $filePath);

                    // Generate a unique productImageId for each image
                    $reviewImageId = substr($baseReviewImgId, 0, -4) . str_pad($imgIndex, 4, '0', STR_PAD_LEFT);

                    $imageRecord = [
                        'review_img_id' => $reviewImageId,
                        'review_img_path' => $relativePath,
                        'review_id' => $reviewId
                    ];
                    

                    $reviewImgDA->addReviewImage($imageRecord);
                    $uploadedPaths[] = $relativePath;
                    
                    $imgIndex++;
                }
            }
        }
    }

    // Redirect to a success page
    header("Location: /views/product/productDetail.php?id=$productId&success=1");
    exit;
}
?>
