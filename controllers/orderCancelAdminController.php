<?php
// Include required database files
require_once(__DIR__ . '/../includes/database/orderDA.php');
require_once(__DIR__ . '/../includes/database/refundDA.php');
require_once(__DIR__ . '/../includes/utilities/generateRefundId.php');
// Initialize the OrderDA class
$orderDA = new OrderDA();
$refundDA = new RefundDA();
// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $orderID = isset($_POST['orderID']) ? trim($_POST['orderID']) : null;
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : null;
    $adminComments = isset($_POST['admin_comments']) ? trim($_POST['admin_comments']) : null;
    $totalAmount = isset($_POST['totalAmount']) ? trim($_POST['totalAmount']) : null;
    // Validate required fields
    if (!$orderID || !$reason) {
        echo "Error: Missing required fields.";
        exit;
    }

    $orderUpdateData = [
        'ORDERID' => $orderID,
        'STATUS' => "CANCELLED",
    ];
    $orderResult = $orderDA->updateOrderStatus($orderUpdateData);
    if ($orderResult) {
        $refundID = generateRefundId();
        // Get form data
    $refundAmount = $_POST['totalAmount'] ?? 0.0;
    $actionMadeBy = "ADMIN";
    // Prepare refund data
    $refundData = [
        'refundID' => $refundID,
        'orderID' => $orderID,
        'refundAmount' => $refundAmount,
        'reasonForRefund' => $reason,
        'reasonDesc' => $adminComments,
        'actionMadeBy' => $actionMadeBy,
    ];

    // Insert refund record
    $insertSuccess = $refundDA->addRefund($refundData);
    if ($insertSuccess) {
        // Redirect on success
        header("Location: /views/admin/orderListing.php");
        exit;
    } else {
        echo "Error: Failed to insert refund details.";
    }
    } else {
        echo "Failed to update order status.";
    }
    
} else {
    // Redirect back to the order list if accessed without a POST request
    header("Location: /views/admin/orderListing.php");
    exit;
}
