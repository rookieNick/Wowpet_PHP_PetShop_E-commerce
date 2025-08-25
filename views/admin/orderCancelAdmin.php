<?php
// Include the necessary files
require_once(__DIR__ . '/../../includes/database/orderDA.php');
require_once(__DIR__ . '/../../includes/database/productImgDA.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/database/productDA.php');

// Initialize the required classes
$orderDA = new OrderDA();
$orderLineDA = new OrderLineDA();
$productDA = new ProductDA();
$productImgDA = new ProductImgDA();

// Get the order ID from the URL (GET request)
$orderIDString = isset($_GET['orderId']) ? $_GET['orderId'] : null;

// Initialize variables
$orderRecords = [];
$shippingFee = 25.00;  // Default shipping fee
$sstRate = 0.06;       // SST rate (6%)
$status = "";          // Initialize status
$subtotal = 0;         // Initialize subtotal
$sstAmount = 0;        // Initialize SST amount
$totalAmount = 0;      // Initialize total amount
$paid = false;
// Check if an order ID is provided
if ($orderIDString) {
    $totalAmount = 0;
    $subtotal = 0;
    $sstAmount = 0;
    $status = "";
    // Fetch the order records for the given order ID
    $orderRecords = $orderDA->getOrdersByOrderId($orderIDString);

    if ($orderRecords != null) {
        // Fetch the order lines for the given order ID (products)
        $orderLines = $orderLineDA->getOrderLineByOrderId($orderIDString);
        $totalAmount = $orderRecords['TOTALAMOUNT']; // This will set the initial total amoun
        if($totalAmount !=0){
            $paid = true;
        }
        // Initialize an array to hold product details
        $productDetails = [];

        // Fetch the order lines for the given order ID (products)
        foreach ($orderLines as $orderLine) {
            $productID = $orderLine['PRODUCTID'];
            $productQty = $orderLine['PRODUCTQTY'];
          
            $product = $productDA->getProductById($productID); // Assuming a method exists to get product by ID
            // Get the product name and price
            $productName = $product['NAME']; // Assuming 'NAME' is the column for product name
            $productPrice = $product['UNITPRICE']; // Assuming 'PRICE' is the column for product price
            $subtotal += ($productPrice * $productQty);
            $productImg = $productImgDA->getImagesByProductId($productID);
            $imagePath = '/assets/uploads/placeholder.jpg'; // Default placeholder

            if (!empty($productImg) && isset($productImg[0]['imagePath'])) {
                $imagePath = $productImg[0]['imagePath']; // Use the exact path from the database
                $imageFullPath = $_SERVER['DOCUMENT_ROOT'] . $imagePath;

                if (!file_exists($imageFullPath)) {
                    error_log("Image not found at path: $imageFullPath");
                    $imagePath = '/assets/uploads/placeholder.jpg'; // Fallback
                }
            }

            // Add product details to the array
            $productDetails[] = [
                'orderLineID' => $orderLine['ORDERLINEID'],
                'productID' => $productID,
                'quantity' => $productQty,
                'productName' => $productName, // Add product name
                'productPrice' => $productPrice, // Add product price
                'productImage' => $imagePath,
            ];
        }
        if($orderRecords['STATUS'] == "UNPAID" || !$paid){
            $totalAmount+=$subtotal;
        }
        // Calculate SST amount
        $sstAmount = round($subtotal * $sstRate, 2);

        // Determine total amount based on order status
        $status = $orderRecords['STATUS'];
        if ($status === "UNPAID" || !$paid) {
            $totalAmount = round($totalAmount + $sstAmount + $shippingFee, 2);
        } elseif ($status === "PAID") {
            $totalAmount = $totalAmount; // Shipping and SST already accounted
        } else {
            $totalAmount = $totalAmount;
            echo "Warning: Unexpected order status encountered.";
        }
    } else {
        echo "No products found for this order.";
    }
} else {
    echo "Invalid or missing order ID.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="../../assets/css/orderDetails.css" />
    <link rel="stylesheet" href="../../assets/css/orderCancellation.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Order Cancellation</title>
    <?php include '../../templates/header.php'; ?>
</head>

<body>
    <section class="order-details-section">
        <div class="order-details-container">
            <div class="order-header">
                <h5>Order Details (ADMIN)</h5>
            </div>
            <div class="order-info">
                <div class="order-id">
                    <p><strong>Order ID:</strong> <?= htmlspecialchars($orderIDString) ?></p>
                    <p><strong>Order Date:</strong> <?= htmlspecialchars($orderRecords['ORDERDATE']) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($status) ?></p>
                </div>

                <div class="products-list">
                    <?php if (!empty($productDetails)) { ?>
                        <?php foreach ($productDetails as $orderDetail) { ?>
                            <div class="product-card">
                                <div class="product-row">
                                    <img src="<?= htmlspecialchars($orderDetail['productImage'] ?? '/assets/uploads/placeholder.jpg') ?>"
                                        alt="<?= htmlspecialchars($orderDetail['productName'] ?? 'Product Image') ?>"
                                        class="product-image" />

                                    <div class="product-details">
                                        <p><strong>Product ID:</strong> <?= htmlspecialchars($orderDetail['productID'] ?? 'Not available') ?></p>
                                        <p><strong>Product Name:</strong> <?= htmlspecialchars($orderDetail['productName'] ?? 'Not available') ?></p>
                                        <p><strong>Qty:</strong> <?= htmlspecialchars($orderDetail['quantity'] ?? 'Not available') ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p>No products found for this order.</p>
                    <?php } ?>
                </div>

                <div class="order-summary">
                    <div class="summary-item">
                        <p>Shipping Fee</p>
                        <p>RM <?= number_format($shippingFee, 2) ?></p>
                    </div>
                    <div class="summary-item">
                        <p>SST 6%</p>
                        <p>RM <?= number_format($sstAmount, 2) ?></p>
                    </div>
                    <div class="summary-item">
                        <p><strong>Total</strong></p>
                        <p><strong>RM <span id="totalAmount"><?= number_format($totalAmount, 2) ?></span></strong></p>
                    </div>
                </div>

                <div class="cancellation-details">
                    <h3>Cancellation Request</h3>
                </div>

                <form method="POST" action="../../controllers/orderCancelAdminController.php">
    <input type="hidden" name="orderID" value="<?= htmlspecialchars($orderIDString) ?>">
    <input type="hidden" name="totalAmount" value="<?= htmlspecialchars($totalAmount) ?>">
    
    <div class="form-section">
        <label for="reason">Reason for Cancellation:</label>
        <select id="reason" name="reason" required>
            <option value="">Select Reason</option>
            <option value="OUT_OF_STOCK">Out of Stock</option>
            <option value="PAYMENT_ISSUE">Payment Issue</option>
            <option value="CUSTOMER_REQUEST">Customer Requested Cancellation</option>
            <option value="SUPPLIER_DELAY">Supplier Delay</option>
            <option value="QUALITY_ISSUE">Product Quality Issue</option>
            <option value="SHIPPING_RESTRICTION">Shipping Restriction</option>
            <option value="OTHERS">Others</option>
        </select>
    </div>

    <div class="form-section">
        <label for="admin_comments">Admin Comments:</label>
        <textarea id="admin_comments" name="admin_comments" rows="4" placeholder="Leave comments for the customer"></textarea>
    </div>
    <div class="button-container">
        <a href="orderListing.php" class="back-btn">Back</a>
        <button class="submit-btn">Submit</button>
    </div>
</form>
            </div>
        </div>
    </section>

    <?php include '../../templates/footer.php'; ?>
</body>

</html>