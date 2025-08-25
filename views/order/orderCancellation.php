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
         $totalAmount = $orderRecords['TOTALAMOUNT'];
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
            //$subtotal += $orderLine['SUBTOTAL'];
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

// Fetch product image for each order product
$productImgDA = new ProductImgDA();  // Initialize the ProductImgDA class
$orderRecordsWithImages = [];

// foreach ($_SESSION['order']['products'] as $orderRecord) {
//     // Get the images for the product
//     $productImages = $productImgDA->getImagesByProductId($orderRecord['PRODUCTID']);

//     // Store the product images along with other product details
//     $orderRecord['PRODUCTIMAGES'] = $productImages;  // Add the images to the product data
//     $orderRecordsWithImages[] = $orderRecord;  // Add to the array with images
// }



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="../../assets/css/orderDetails.css" />
    <link rel="stylesheet" href="../../assets/css/orderCancellation.css" />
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
                    <p><strong>Order ID:</strong> <?= htmlspecialchars($orderIDString) ?></p>
                    <p><strong>Order Date:</strong> <?= htmlspecialchars($orderRecords['ORDERDATE']) ?></p>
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

                <!-- Order Cancellation Form -->
                <form id="returnForm" method="POST" action="../../controllers/orderCancellationController.php" enctype="multipart/form-data">
                    <input type="hidden" name="orderID" value="<?= htmlspecialchars($orderIDString) ?>">
                    <input type="hidden" name="accountId" value="<?= htmlspecialchars($orderRecords['ACCOUNTID']) ?>">
                    <input type="hidden" name="refundAmount" value="<?= number_format($totalAmount, 2) ?>">

                    <!-- Reason for Cancellation -->
                    <div class="form-section">
                        <h2>Reason for Cancellation</h2>
                        <label for="reason">Reason:</label>
                        <select id="reason" name="reason" required>
                            <option value="">Select Reason</option>
                            <option value="CHANGE_OF_MIND">Changed Mind</option>
                            <option value="PRODUCT_DAMAGED">Damaged Item</option>
                            <option value="NOT_AS_DESCRIBED">Not as Described</option>
                            <option value="DELAYED">Delayed Shipping</option>
                            <option value="OTHERS">Others</option>
                        </select>

                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="4" placeholder="Leave your comments here (optional)"></textarea>
                    </div>

                    <!-- Optional File Upload Section (Multiple Images for Product Condition) -->
                    <div class="form-section">
                        <h2>Product Condition Images</h2>
                        <label for="product_images">Upload Images (Optional):</label>
                        <input type="file" id="product_images" name="product_images[]" accept="image/*" multiple>
                        <small>Max size: 2MB each. Accepted formats: JPG, PNG, GIF.</small>
                    </div>

                    <!-- Image Preview Section -->
                    <div class="form-section">
                        <h2>Selected Images for Preview</h2>
                        <div id="imagePreviews"></div> <!-- This will display the uploaded images -->
                    </div>

                    <!-- Refund Details (Only if Paid) -->
                    <?php if (strtolower($status) === 'paid') : ?>
                        <div class="form-section">
                            <h2>Refund Details</h2>
                            <p>Refund Amount: <strong>RM <?= number_format($totalAmount, 2); ?></strong></p>
                            <p>Refund To: User Wallet</p>
                            <!-- <label for="email">Email for Refund Confirmation:</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your email"> -->
                        </div>
                    <?php endif; ?>
                    <div class="button-container">
                        <a href="orderHistory.php" class="back-btn">Back </a>

                        <button class="submit-btn">Submit</button>
                    </div>
            </div>
        </div>
    </section>

    <?php include '../../templates/footer.php'; ?>
</body>

</html>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enable submit button when reason is selected
        document.getElementById('reason').addEventListener('change', function() {
            const submitButton = document.querySelector('.submit-btn');
            submitButton.disabled = !this.value;
        });
    });

    // Function to display image previews
    document.getElementById('product_images').addEventListener('change', function(e) {
        const files = e.target.files;
        const previewContainer = document.getElementById('imagePreviews');

        previewContainer.innerHTML = ''; // Clear previous previews

        Array.from(files).forEach(file => {
            const reader = new FileReader();

            reader.onload = function(event) {
                const imgElement = document.createElement('img');
                imgElement.src = event.target.result;
                imgElement.style.width = '100px'; // Set the preview image size
                imgElement.style.marginRight = '10px';
                previewContainer.appendChild(imgElement);
            };

            reader.readAsDataURL(file);
        });
    });
</script>