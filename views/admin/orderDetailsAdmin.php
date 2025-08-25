<?php
// Include the necessary files
require_once(__DIR__ . '/../../includes/database/orderDA.php');
require_once(__DIR__ . '/../../includes/database/productImgDA.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/database/refundDA.php');
// Initialize the required classes
$orderDA = new OrderDA();
$orderLineDA = new OrderLineDA();
$productDA = new ProductDA();
$productImgDA = new ProductImgDA();
$refundDA = new RefundDA();
// Get the order ID(s) from the URL (GET request)
$orderIDString = isset($_GET['orderId']) ? $_GET['orderId'] : null;

// Initialize variables
$orderRecords = [];
$shippingFee = 25.00;  // Default shipping fee
$sstRate = 0.06;       // SST rate (6%)
$status = "";          // Initialize status
$subtotal = 0;         // Initialize subtotal
$sstAmount = 0;        // Initialize SST amount
$totalAmount = 0;      // Initialize total amount
$enoughStock = "YES";  // Initialize stock status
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
        $totalAmount = $orderRecords['TOTALAMOUNT'];
        if($totalAmount !=0){
            $paid = true;
        }
        $refundDetails = $refundDA->getRefundsByOrderId($orderIDString);
        if($refundDetails!=null){
            $refundReason = $refundDetails[0]['REASONFORREFUND'];
            $actionMadeBy = $refundDetails[0]['ACTIONMADEBY'];
        }
       
        // Fetch the order lines for the given order ID (products)
        $orderLines = $orderLineDA->getOrderLineByOrderId($orderIDString);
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
            $imagePath = '/assets/uploads/placeholder.jpg'; // Default placeholder
            $productImg = $productImgDA->getImagesByProductId($productID);
            if (!empty($productImg) && isset($productImg[0]['imagePath'])) {
                $imagePath = $productImg[0]['imagePath']; // Use the exact path from the database
                $imageFullPath = $_SERVER['DOCUMENT_ROOT'] . $imagePath;

                if (!file_exists($imageFullPath)) {
                    error_log("Image not found at path: $imageFullPath");
                    $imagePath = '/assets/uploads/placeholder.jpg'; // Fallback
                }
            }

            $productStock = $product['STOCKQTY'];
            if ($productQty > $productStock) {
                $enoughStock = "NO";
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
            $totalAmount += $subtotal;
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <?php include '../../templates/header.php'; ?>
</head>

<body>
    <section class="order-details-section">
        <div class="order-details-container">
            <div class="order-header">
                <h5>Order Details</h5>
            </div>

            <div class="order-info">
                <div class="order-id">
                    <p><strong>Account ID:</strong>
                        <a href="../user/profile.php?<?= urlencode(htmlspecialchars($orderRecords['ACCOUNTID'])) ?>">
                            <?= htmlspecialchars($orderRecords['ACCOUNTID']) ?>
                        </a>
                    </p>
                    <p><strong>Order ID:</strong> <?= htmlspecialchars($orderIDString) ?></p>
                    <p><strong>Order Date:</strong> <?= htmlspecialchars($orderRecords['ORDERDATE']) ?></p>
                    <br />
                    <?php if ($status === "CANCELLED") { ?>
                        <p><strong>Order Cancelled Reason:</strong> <?= htmlspecialchars($refundReason) ?></p>
                        <p><strong>Action Made By : </strong> <?= htmlspecialchars($actionMadeBy) ?></p>
                    <?php } ?>
                    <?php if ($status === "REJECTED") { ?>
                        <p><strong>Your refund request is </strong> <?= htmlspecialchars($status) ?></p>
                    <?php } ?>
                </div>

                <div class="products-list">
                    <?php if (!empty($productDetails)) { ?>
                        <?php foreach ($productDetails as $orderDetail) { ?>
                            <div class="product-card">
                                <div class="product-row">
                                    <img src="<?= htmlspecialchars($orderDetail['productImage'] ?? '/assets/uploads/placeholder.jpg') ?>"
                                        alt="<?= htmlspecialchars($orderDetail['productName'] ?? 'Product Image') ?>"
                                        class="product-image" />

                                    <!-- Product Details -->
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
                        <p><strong>RM <?= number_format($totalAmount, 2) ?></strong></p>
                    </div>
                </div>



                <!-- Back Button -->
                <div class="back-btn-container">
                    <a href="orderListing.php" class="back-btn">Back to Order List</a>
                </div>
            </div>
        </div>
    </section>

    <?php include '../../templates/footer.php'; ?>
</body>

</html>