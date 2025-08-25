<?php
// Include the necessary files
require_once(__DIR__ . '/../../includes/database/orderDA.php');
require_once(__DIR__ . '/../../includes/database/productImgDA.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/database/refundDA.php');
require_once(__DIR__ . '/../../includes/database/refundImgDA.php');

// Initialize the required classes
$orderDA = new OrderDA();
$orderLineDA = new OrderLineDA();
$productDA = new ProductDA();
$productImgDA = new ProductImgDA();
//refundDA
$refundDA = new RefundDA();
$refundImgDA = new RefundImgDA();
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
$enoughStock = "yes";  // Initialize stock status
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
        $totalAmount = $orderRecords['TOTALAMOUNT']; // This will set the initial total amount
        if($totalAmount !=0){
            $paid = true;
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
        if($orderRecords['STATUS']== "UNPAID" || !$paid ){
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
            $totalAmount = $totalAmount; // Shipping and SST already accounted
            echo "Warning: Unexpected order status encountered.";
        }
    } else {
        echo "No products found for this order.";
    }
} else {
    echo "Invalid or missing order ID.";
}

//get refund information
$refundOrder = $refundDA->getRefundsByOrderId($orderIDString);
// Check if refund details exist for the order
if ($refundOrder != null && !empty($refundOrder)) {
    // Loop through the refund information and display it
    foreach ($refundOrder as $refund) {
        $refundID = $refund['REFUNDID'];
        $refundAmount = number_format($refund['REFUNDAMOUNT'], 2);
        $refundDate = $refund['REFUNDDATE'];
        $reasonForRefund = $refund['REASONFORREFUND'];
        $reasonDesc = $refund['REASONDESC'] ?: 'No description provided';
    }
} else {
    echo "<p>No refund information available for this order.</p>";
}

//get refund image if have
$refundImg = $refundImgDA->getImagesByRefundID($refund['REFUNDID']);
$refundImagePath = '/assets/uploads/placeholder.jpg'; // Default placeholder



if (!empty($refundImg) && isset($refundImg[0]['IMAGEPATH'])) {
    $refundImagePath = $refundImg[0]['IMAGEPATH']; // Use the exact path from the database
    $refundImageFullPath = $_SERVER['DOCUMENT_ROOT'] . $refundImagePath;  // Path for refund image

    if (!file_exists($refundImageFullPath)) {
        error_log("Refund image not found at path: $refundImageFullPath");
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="../../assets/css/orderDetails.css" />
    <link rel="stylesheet" href="../../assets/css/orderCancellation.css" />
    <link rel="stylesheet" href="../../assets/css/orderRefundApproval.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <?php include '../../templates/header.php'; ?>
</head>

<body>
    <section class="order-details-section">
        <div class="order-details-container">
            <div class="order-header">
                <h5>Request For Order Refund</h5>
            </div>
            <div class="order-info">
                <div class="order-id">
                    <p><strong>Account ID:</strong>
                        <a href="../user/profile.php?<?= urlencode(htmlspecialchars($orderRecords['ACCOUNTID'])) ?>">
                            <?= htmlspecialchars($orderRecords['ACCOUNTID']) ?>
                        </a>
                    </p>
                    <p><strong>Refund ID :</strong> <?= htmlspecialchars($refund['REFUNDID'])  ?></p>
                    <p><strong>Order ID :</strong> <?= htmlspecialchars($orderIDString) ?></p>
                    <p><strong>Order Date :</strong> <?= htmlspecialchars($orderRecords['ORDERDATE']) ?></p>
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
                <div class="refund-info">
                    <h5>Refund Information</h5>
                    <div class="refund-detail">
                        <p><strong>Refund Amount:</strong> RM <?= $refundAmount ?></p>
                    </div>
                    <div class="refund-detail">
                        <p><strong>Refund Date:</strong> <?= htmlspecialchars($refundDate) ?></p>
                    </div>
                    <div class="refund-detail">
                        <p><strong>Reason for Refund:</strong> <?= htmlspecialchars($reasonForRefund) ?></p>
                    </div>
                    <div class="refund-detail">
                        <p><strong>Description:</strong> <?= htmlspecialchars($reasonDesc) ?></p>
                    </div>
                    <!-- Refund Image -->
                    <img src="<?= htmlspecialchars($refundImagePath) ?>" alt="Refund Image" class="product-image" />

                    <!-- Modal for enlarging the image -->
                    <div id="imageModal" class="modal" style="display: none;">
                        <span class="close" id="closeModal">&times;</span>
                        <img class="modal-content" id="modalImage">
                        <div id="caption"></div>
                    </div>
                </div>
                <div class="button-container">
                    <!-- Form to handle approval/rejection -->
                    <form method="POST" action="../../controllers/orderRefundApprovalController.php">
                        <!-- Include order and refund IDs as hidden fields -->
                        <input type="hidden" name="accountId" value="<?= htmlspecialchars($orderRecords['ACCOUNTID']) ?>">
                        <input type="hidden" name="orderId" value="<?= htmlspecialchars($orderIDString) ?>">
                        <input type="hidden" name="refundId" value="<?= htmlspecialchars($refund['REFUNDID']) ?>">
                        <input type="hidden" name="totalAmount" value="<?= htmlspecialchars($totalAmount) ?>">
                        <input type="hidden" name="paid" value="<?= htmlspecialchars($paid) ?>">
                        <!-- Approve Button -->
                        <button type="submit" name="action" value="approve" class="submit-btn">Approve</button>
                        <!-- Reject Button -->
                        <button type="submit" name="action" value="reject" class="submit-btn">Reject</button>
                    </form>
                    <a href="orderListing.php" class="back-btn">Back</a>
                </div>
                <?php include '../../templates/footer.php'; ?>
</body>

</html>
<script>
    // Get the modal
    var modal = document.getElementById("imageModal");

    // Get the refund image and insert it inside the modal
    var refundImg = document.querySelector(".refund-info .product-image"); // Select refund image
    var modalImg = document.getElementById("modalImage");
    var captionText = document.getElementById("caption");

    // When the user clicks on the refund image, open the modal
    refundImg.onclick = function() {
        modal.style.display = "block";
        modalImg.src = this.src; // Get the clicked image src
        captionText.innerHTML = this.alt; // Optional caption
    }

    // Get the <span> element that closes the modal
    var span = document.getElementById("closeModal");

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }

    // When the user clicks anywhere outside the image, close the modal
    modal.onclick = function(event) {
        if (event.target === modal) { // Check if the user clicked on the modal background
            modal.style.display = "none";
        }
    }
</script>