<?php
session_start();
require_once(__DIR__ . '/../../includes/database/orderDA.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/database/productDA.php');

// Simulating logged-in user account ID for testing
$accountId = $_SESSION['user']['id']; // Replace with dynamic account fetching logic
$shippingFee = 25;
$sstRate = 0.06;
$totalAmount = 0;
$orderDA = new OrderDA();
$orderLineDA = new OrderLineDA();
$productDA = new ProductDA();
$orderList = $orderDA->getOrdersByAccountId($accountId); // Fetch orders
$paid = false;
$ordersGrouped = []; // Grouping orders by ID

if ($orderList) {
    foreach ($orderList as $order) {
        $orderId = $order['ORDERID'];
        $status = $order['STATUS'];
        $totalAmount = $order['TOTALAMOUNT'];
        if($totalAmount !=0){
            $paid = true;
        }
        // Initialize subtotal for the specific order
        $subtotal = 0;

        // Fetch order line details for the current order ID
        $orderLineDetails = $orderLineDA->getOrderLineByOrderId($orderId);
        foreach ($orderLineDetails as $orderLine) {
            $productID = $orderLine['PRODUCTID'];
            $productQty = $orderLine['PRODUCTQTY'];

            $product = $productDA->getProductById($productID);
            $productPrice = $product['UNITPRICE'];
            $subtotal += ($productPrice * $productQty);
        }

        // Calculate SST and total amount for the current order
        $sstAmount = round($subtotal * $sstRate, 2);
        if ($status === "UNPAID" || !$paid) {
            $totalAmount = round($subtotal + $sstAmount + $shippingFee, 2);
        } elseif ($status === "PAID") {
            $totalAmount = $totalAmount;
        } else {
            $totalAmount = $totalAmount; // Default or unexpected status handling
        }

        // Assign grouped data
        $ordersGrouped[$orderId] = [
            'details' => [
                'shippingAddress' => $order['SHIPPINGADDRESS'] ?? 'N/A',
                'status' => $status,
                'totalAmount' => $totalAmount,
            ],
        ];
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Order History</title>
    <link rel="stylesheet" href="../../assets/css/orderHistory.css" />
    <?php include '../../templates/header.php'; ?>
</head>

<body>
    <section class="order-history-container">
        <div class="container">
            <div class="header">
                <h5>Order History</h5>
            </div>
            <div class="order-list">
                <?php if (!empty($ordersGrouped)): ?>
                    <?php foreach ($ordersGrouped as $orderId => $orderData): ?>
                        <div class="order-item">
                            <div class="order-info">
                                <p><span class="order-id-label"><strong>Order ID:</strong></span> <?= htmlspecialchars($orderId) ?></p>
                                <p><strong>Shipping Address:</strong> <?= htmlspecialchars($orderData['details']['shippingAddress']) ?></p>
                                <p><strong>Status:</strong>
                                    <?php
                                    $statusClass = ($orderData['details']['status'] == 'Paid') ? 'status-paid' : 'status-unpaid';
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($orderData['details']['status']) ?></span>
                                </p>
                                <p><strong>Total Payment:</strong> RM <?= number_format($orderData['details']['totalAmount'], 2) ?></p>
                            </div>

                            <div class="order-actions">
                                <a href="orderDetails.php?orderId=<?= urlencode($orderId) ?>" class="button primary">View Order Details</a>
                                <?php if ($orderData['details']['status'] !== "WAITFORAPPROVAL" && $orderData['details']['status'] !== "CANCELLED"): ?>
                                    <a href="orderCancellation.php?orderId=<?= urlencode($orderId) ?>" class="button danger">Cancel Order</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No orders found.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</body>

</html>
