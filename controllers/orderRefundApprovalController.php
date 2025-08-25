<?php
// Include necessary files
require_once(__DIR__ . '/../includes/database/orderDA.php');
require_once(__DIR__ . '/../includes/database/userDA.php');
// Initialize the Data Access classes
$orderDA = new OrderDA();
$userDA = new UserDA();
// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the form inputs
    $orderId = isset($_POST['orderId']) ? htmlspecialchars($_POST['orderId']) : null;
    $refundId = isset($_POST['refundId']) ? htmlspecialchars($_POST['refundId']) : null;
    $userId = isset($_POST['accountId']) ? htmlspecialchars($_POST['accountId']) : null;
    $action = isset($_POST['action']) ? htmlspecialchars($_POST['action']) : null;
    $refundAmount = isset($_POST['totalAmount']) ? htmlspecialchars($_POST['totalAmount']) : null;
    $paid = isset($_POST['paid']) ? htmlspecialchars($_POST['paid']) : null;
    // Validate inputs
    if ($orderId && $refundId && in_array($action, ['approve', 'reject'])) {
        // Prepare the order status based on the action
        $orderStatus = ($action === 'approve') ? 'CANCELLED' : 'REJECTED';

        // Update order status if refund update is successful
            $orderUpdateData = [
                'ORDERID' => $orderId,
                'STATUS' => $orderStatus,
            ];
            $orderResult = $orderDA->updateOrderStatus($orderUpdateData);


            if ($action === 'approve' && $refundAmount > 0 && $paid == true) {
                $user = $userDA->getRecord($userId);
                if($user){
                    $currentWalletBalance = $user['wallet'];

                    // Calculate the new wallet balance
                    $newWalletBalance = $currentWalletBalance + $refundAmount;
    
                    // Update the user's wallet balance
                    $updateWalletResult = $userDA->updateUserBalance($userId, $newWalletBalance);
                }
            }
            if ($orderResult && $updateWalletResult) {
                echo "Refund request processed successfully. Order status updated to $orderStatus.";
                // Optionally redirect
                header('Location: /views/admin/orderListing.php');
                exit();
            } else {
                header('Location: /views/admin/orderListing.php');
                exit();
                echo "Failed to update order status.";
            }
       
    } else {
        echo "Invalid input. Please try again.";
    }
} else {
    echo "Invalid request method.";
}
?>