<?php
require_once(__DIR__ . '/../includes/database/refundDA.php');
require_once(__DIR__ . '/../includes/database/refundImgDA.php');
require_once(__DIR__ . '/../includes/database/orderDA.php');
require_once(__DIR__ . '/../includes/utilities/generateRefundId.php');
require_once(__DIR__ . '/../includes/utilities/generateRefundImgId.php');

// Define the relative upload directory (from the web root)
$uploadDir = __DIR__ . '/../assets/uploads/refundProductImage/';
// Ensure the directory exists or create it
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Generate a unique refund ID
    $refundDA = new RefundDA();
    $refundImgDA = new RefundImgDA();
    $orderDA = new OrderDA();
    $refundID = generateRefundId();

    // Get form data
    $orderID = $_POST['orderID'] ?? null;
    $refundAmount = $_POST['refundAmount'] ?? 0.0;
    $reason = $_POST['reason'] ?? null;
    $description = $_POST['description'] ?? null;
    $email = $_POST['email'] ?? null;
    $actionMadeBy = "CUSTOMER";
    // Prepare refund data
    $refundData = [
        'refundID' => $refundID,
        'orderID' => $orderID,
        'refundAmount' => $refundAmount,
        'reasonForRefund' => $reason,
        'reasonDesc' => $description,
        'actionMadeBy' => $actionMadeBy,
    ];

    // Insert refund record
    $insertSuccess = $refundDA->addRefund($refundData);

    if ($insertSuccess) {
        echo "Refund request submitted successfully. Your refund ID is: $refundID.";

        // Handle image uploads
        $refundImages = [];
        if (isset($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
            $files = $_FILES['product_images'];

            foreach ($files['name'] as $key => $fileName) {
                $fileTmpName = $files['tmp_name'][$key];
                $fileSize = $files['size'][$key];
                $fileType = mime_content_type($fileTmpName);

                if ($fileSize > 2 * 1024 * 1024) {
                    echo "File size exceeds the 2MB limit.";
                    continue;
                }

                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!in_array($fileType, $allowedTypes)) {
                    echo "Invalid file type. Only JPEG, PNG, and GIF are allowed.";
                    continue;
                }

                // Use the refund ID as the base for the image name
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFileName = $refundID . "_" . uniqid() . '.' . $fileExtension;
                $uploadPath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpName, $uploadPath)) {
                    $refundImageID = generateRefundImageId();

                    $refundImages[] = [
                        'refundImageID' => $refundImageID,
                        'imagePath' => '/assets/uploads/refundProductImage/' . $newFileName,  // Relative path
                        'refundID' => $refundID
                    ];

                    echo "Image uploaded successfully: $newFileName";
                } else {
                    echo "Failed to move uploaded file.";
                }
            }

            // Insert refund images
            foreach ($refundImages as $refundImage) {
                $insertImageSuccess = $refundImgDA->addRefundImage($refundImage);
                if (!$insertImageSuccess) {
                    echo "Failed to add refund image: " . $refundImage['refundImageID'];
                } else {
                    echo "Refund image added successfully: " . $refundImage['refundImageID'];
                }
            }
        }
    } else {
        echo "Error processing refund request. Please try again.";
    }

 // Get the current status of the order
$currentOrderStatus = $orderDA->getOrderStatus($orderID);

if ($currentOrderStatus !== 'REFUNDED') {
    $updateOrderData = [
        'ORDERID' => $orderID,
        'STATUS' => 'WAITFORAPPROVAL'
    ];

    // Call the update method
    $orderUpdateSuccess = $orderDA->updateOrderStatus($updateOrderData);

    if ($orderUpdateSuccess) {
        echo "Order status updated to refunded.";
    } else {
        echo "Failed to update order status.";
    }
} else {
    echo "Order has already been refunded.";
}
header('Location: /views/order/orderHistory.php');
exit();
}
