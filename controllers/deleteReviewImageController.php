<?php 
require_once(__DIR__ . '/../includes/database/reviewDA.php');
require_once(__DIR__ . '/../includes/database/reviewImgDA.php');
require_once(__DIR__ . '/../includes/utilities/generateReviewId.php');
require_once(__DIR__ . '/../includes/utilities/generateReviewImgId.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $input = json_decode(file_get_contents('php://input'), true);
    $reviewImgId = $input['review_img_id'] ?? '';

    if (!$reviewImgId) {
        echo json_encode(['success' => false, 'message' => 'Invalid image ID.']);
        exit;
    }

    $reviewImgDA = new ReviewImgDA();
    $imageRecord = $reviewImgDA->getImagesByReviewImgId($reviewImgId);

    if ($imageRecord) {
        $filePath = __DIR__ . '/..' . $imageRecord['review_img_path'];

        // Delete the file from the server
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Remove the record from the database
        $success = $reviewImgDA->deleteImageByImageId($reviewImgId);

        if ($success) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete the image from the database.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Image record not found.']);
    }
    exit;
}
?>
